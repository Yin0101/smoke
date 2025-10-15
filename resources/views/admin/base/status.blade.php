<div class="form-group row mt-5">
    <label class="col-md-2 col-form-label" for="text-input">Status</label>
    <div class="col-md-10">
        <div class="mb-3">
            <b-form-radio-group
            id="status"
            ref="status"
            buttons
            button-variant="outline-primary"
            v-model="status.selected"
            :options="status.options"
            name="is_show" />
        </div>
        <div v-if="status.selected == 1" class="">
            <div></div>
            <table class="common-tb">
                <tr>
                    <th>Publish at</th>
                    <td>
                        <div class="position-relative">
                            <date-picker class="d-inline-block" v-model="record.publish_at" name="publish_at" autocomplete="off" format="yyyy-MM-dd HH:mm" :auto-apply="true"></date-picker>
                        </div>
                    </td>
                </tr>
                <tr>
                    <th>Offline at</th>
                    <td>
                        <div class="position-relative">
                            <date-picker class="d-inline-block" v-model="record.offline_at" name="offline_at" autocomplete="off" format="yyyy-MM-dd HH:mm" :auto-apply="true"></date-picker>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>
@section('js-before')
@parent
<script>
    mixins.push({
        mounted(){
            if(!this.record.publish_at){
                this.record.publish_at = moment().toDate();
            }
        }
    })
</script>
@endsection